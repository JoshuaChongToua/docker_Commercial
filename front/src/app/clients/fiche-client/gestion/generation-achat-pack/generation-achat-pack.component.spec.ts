import { ComponentFixture, TestBed } from '@angular/core/testing';

import { GenerationAchatPackComponent } from './generation-achat-pack.component';

describe('GenerationAchatPackComponent', () => {
  let component: GenerationAchatPackComponent;
  let fixture: ComponentFixture<GenerationAchatPackComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [GenerationAchatPackComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(GenerationAchatPackComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
