import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CrpcenAssociationComponent } from './crpcen-association.component';

describe('CrpcenAssociationComponent', () => {
  let component: CrpcenAssociationComponent;
  let fixture: ComponentFixture<CrpcenAssociationComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CrpcenAssociationComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CrpcenAssociationComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
