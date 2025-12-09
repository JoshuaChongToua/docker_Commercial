import { ComponentFixture, TestBed } from '@angular/core/testing';

import { LiaisonGenapiComponent } from './liaison-genapi.component';

describe('LiaisonGenapiComponent', () => {
  let component: LiaisonGenapiComponent;
  let fixture: ComponentFixture<LiaisonGenapiComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [LiaisonGenapiComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(LiaisonGenapiComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
