import { ComponentFixture, TestBed } from '@angular/core/testing';

import { SuppressionProspectComponent } from './suppression-prospect.component';

describe('SuppressionProspectComponent', () => {
  let component: SuppressionProspectComponent;
  let fixture: ComponentFixture<SuppressionProspectComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [SuppressionProspectComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(SuppressionProspectComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
